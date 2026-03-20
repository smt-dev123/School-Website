const api = useApi();

export const getPartner = async () => {
  const res = await api("partner");
  return res;
};

export const getPartnerId = async (id: string) => {
  const res = await api(`partner/${id}`);
  return res;
};
